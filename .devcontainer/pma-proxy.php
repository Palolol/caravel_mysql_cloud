<?php

declare(strict_types=1);

$listen = 'tcp://0.0.0.0:8081';
$upstream = $argv[1] ?? 'tcp://phpmyadmin:80';

$server = @stream_socket_server($listen, $errno, $errstr);
if (!$server) {
    fwrite(STDERR, "Failed to bind {$listen}: {$errstr} ({$errno})\n");
    exit(1);
}
stream_set_blocking($server, false);

$clients = [];
$peers = [];
$buffers = [];

$closePair = static function ($sock) use (&$clients, &$peers, &$buffers): void {
    $id = (int) $sock;
    $peer = $peers[$id] ?? null;
    unset($clients[$id], $peers[$id], $buffers[$id]);
    @fclose($sock);
    if ($peer !== null) {
        $pid = (int) $peer;
        unset($clients[$pid], $peers[$pid], $buffers[$pid]);
        @fclose($peer);
    }
};

while (true) {
    $read = array_values($clients);
    $read[] = $server;

    $write = [];
    foreach ($buffers as $id => $buf) {
        if ($buf !== '' && isset($clients[$id])) {
            $write[] = $clients[$id];
        }
    }

    $except = null;
    $num = @stream_select($read, $write, $except, 1);
    if ($num === false) {
        break;
    }

    foreach ($read as $sock) {
        if ($sock === $server) {
            $client = @stream_socket_accept($server, 0);
            if (!$client) {
                continue;
            }
            $remote = @stream_socket_client($upstream, $uErr, $uStr, 2);
            if (!$remote) {
                @fclose($client);
                continue;
            }
            stream_set_blocking($client, false);
            stream_set_blocking($remote, false);
            $cid = (int) $client;
            $rid = (int) $remote;
            $clients[$cid] = $client;
            $clients[$rid] = $remote;
            $peers[$cid] = $remote;
            $peers[$rid] = $client;
            $buffers[$cid] = '';
            $buffers[$rid] = '';
            continue;
        }

        $id = (int) $sock;
        if (!isset($clients[$id])) {
            continue;
        }

        $data = @fread($sock, 65536);
        if ($data === false || ($data === '' && @feof($sock))) {
            $peer = $peers[$id] ?? null;
            $pid = $peer !== null ? (int) $peer : null;
            if ($pid === null || ($buffers[$pid] ?? '') === '') {
                $closePair($sock);
            } else {
                unset($clients[$id], $peers[$id], $buffers[$id]);
                @fclose($sock);
                unset($peers[$pid]);
            }
            continue;
        }

        if ($data !== '' && isset($peers[$id])) {
            $pid = (int) $peers[$id];
            $buffers[$pid] .= $data;
        }
    }

    foreach ($write as $sock) {
        $id = (int) $sock;
        if (!isset($clients[$id]) || ($buffers[$id] ?? '') === '') {
            continue;
        }
        $written = @fwrite($sock, $buffers[$id]);
        if ($written === false) {
            $closePair($sock);
            continue;
        }
        if ($written > 0) {
            $buffers[$id] = substr($buffers[$id], $written);
        }
        if ($buffers[$id] === '' && !isset($peers[$id])) {
            unset($clients[$id], $buffers[$id]);
            @fclose($sock);
        }
    }
}
